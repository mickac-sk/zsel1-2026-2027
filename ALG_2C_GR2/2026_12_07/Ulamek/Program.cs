/* 1. Zdefiniować klasę Ulamek z publicznymi polami licznik i mianownik (typ int) oraz konstruktorem ustawiającym obie dane.
 * Dodać publiczną metodę Wartosc() zwracającą wartość ułamka jako double oraz publiczną metodę Pokaz() wypisującą go w postaci licznik/mianownik.
 * 2. Zahermetyzować klasę popez zmiane dostępu do pól i dodac do nich właściwości. Setter mianownika ma odrzucać wartość 0 - w takim wypadku ustawia mianownik na 1. (Poprawic również konstruktor)
 */

class Ulamek
{
    public int licznik;
    public int mianownik;

    public Ulamek(int licznik, int mianownik)
    {
        this.licznik = licznik;
        this.mianownik = mianownik;
    }

    public double Wartosc()
    {
        return (double)licznik / mianownik;
    }

    public void Pokaz()
    {
        Console.WriteLine($"{licznik}/{mianownik}");
    }
}

class Program
{
    static void Main()
    {
        Ulamek u1 = new Ulamek(4, 5);
        Ulamek u2 = new Ulamek(8, 1);
        Ulamek u3 = new Ulamek(0, 52);
        Ulamek u4 = new Ulamek(521, 0);

        u4.Pokaz();
        Console.WriteLine(u4.Wartosc());
        Console.WriteLine();

    }
}