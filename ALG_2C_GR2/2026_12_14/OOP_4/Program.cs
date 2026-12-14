static class Matematyka
{
    public const double PI = 3.14159265358979;

    public static double PoleKola(double promien)
    {
        return PI * promien * promien;
    }

    public static long Silnia(int n)
    {
        long wynik = 1;
        for(int i = 2; i <= n; i++)
        {
            wynik *= i;
        }
        return wynik;
    }
}

class Pudelko<T>
{
    private T zawartosc;
    public void Wloz(T x) { zawartosc = x; }
    public T Wyjmij() { return zawartosc; }
}

class Para
{
    // Napisać klasę generyczną, która przechowuje 2 elementy. Napisać jej konstruktor. Właściwości klasy są tylko do odczytu. Napisać metodę Zamien, która zamienia wartości z A do B i z B do A.
}

class Program
{
    static void Main()
    {
        //Console.WriteLine(Matematyka.PI);
        //Console.WriteLine(Matematyka.PoleKola(7.14));
        //Console.WriteLine(Matematyka.Silnia(9));

        //Pudelko<int> p = new Pudelko<int>();
        //p.Wloz(78);

        //Pudelko<string> p2 = new Pudelko<string>();
        //p2.Wloz("hello");

        //Pudelko<double> p3 = new Pudelko<double>();
        //p3.Wloz(5.15);

        //Pudelko<List<int>> p4 = new Pudelko<List<int>>();
        //List<int> l1 = new List<int>();
        //l1.Add(1);
        //l1.Add(2);
        //l1.Add(3);
        //l1.Add(4);
        //l1.Add(5);
        //p4.Wloz(l1);

        //Console.WriteLine(p.Wyjmij());
        //Console.WriteLine(p2.Wyjmij());
        //Console.WriteLine(p3.Wyjmij());
        //Console.WriteLine(p4.Wyjmij());

        //Pudelko<object> p5 = new Pudelko<object>();
        //p5.Wloz(1);
        //Console.WriteLine($"Pudełko na wszytko: {p5.Wyjmij()}");
        //p5.Wloz("Jakiś tekst");
        //Console.WriteLine($"Pudełko na wszytko: {p5.Wyjmij()}");
        //p5.Wloz(6.66);
        //Console.WriteLine($"Pudełko na wszytko: {p5.Wyjmij()}");

        //List<object> l2 = new List<object>();
        //l2.Add("Hello");
        //l2.Add(4);
    }
}