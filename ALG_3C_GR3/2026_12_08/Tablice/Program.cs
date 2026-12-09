class Tablica
{
    private int[] tablica;
    private int liczbaElementow;

    public Tablica(int liczbaElementow)
    {
        this.liczbaElementow = liczbaElementow;
        tablica = new int[liczbaElementow];
        LosujLiczby(tablica);
    }

    public void WyswietlTablice()
    {
        for(int i = 0; i < liczbaElementow; i++)
        {
            Console.WriteLine($"{i}: {tablica[i]}");
        }
    }

    public int Wyszukaj(int szukana)
    {
        for(int i = 0; i < liczbaElementow; i++)
        {
            if (tablica[i] == szukana)
            {
                return i;
            }
        }
        return -1;
    }

    public int Nieparzyste()
    {
        int liczbaNieparzystych = 0;
        for(int i = 0; i < liczbaElementow; i++)
        {
            if (tablica[i] % 2 != 0)
            {
                liczbaNieparzystych++;
                Console.WriteLine(tablica[i]);
            }
        }
        return liczbaNieparzystych;
    }

    public int Srednia()
    {
        return Suma() / liczbaElementow;
    }

    private int Suma()
    {
        int suma = 0;
        for(int i = 0; i < liczbaElementow; i++)
        {
            suma += tablica[i];
        }
        return suma;
    }

    private void LosujLiczby(int[] tab)
    {
        Random rnd = new Random();
        for(int i = 0; i < liczbaElementow; i++)
        {
            tab[i] = rnd.Next(1, 1001);
        }
    }
}

class Program
{
    static void Main()
    {
        Console.Write("Podaj ilość elementów: ");
        int ilosc = int.Parse(Console.ReadLine());

        Tablica t = new Tablica(ilosc);

        t.WyswietlTablice();
        Console.WriteLine("Liczby nieparzyste:");
        Console.WriteLine("Ilośc nieparzystych: " + t.Nieparzyste());
        Console.WriteLine("Średnia wszystkich elementów: " + t.Srednia());
    }
}